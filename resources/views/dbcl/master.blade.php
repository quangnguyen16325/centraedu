<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') - @endif{{ setting('app.school_name', 'TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN') }}</title>

    <!-- Bootstrap -->
    <link href="{{ url('vendor/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="{{ url('vendor/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <!-- NProgress -->
    <link href="{{ url('vendor/nprogress/nprogress.css') }}" rel="stylesheet">
    <!-- iCheck -->
    <link href="{{ url('vendor/iCheck/skins/flat/green.css') }}" rel="stylesheet">
	
    <!-- bootstrap-progressbar -->
    <link href="{{ url('vendor/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css') }}" rel="stylesheet">
    <!-- JQVMap -->
    <link href="{{ url('vendor/jqvmap/dist/jqvmap.min.css') }}" rel="stylesheet"/>
    <!-- bootstrap-daterangepicker -->
    <link href="{{ url('vendor/bootstrap-daterangepicker/daterangepicker.css') }}" rel="stylesheet">
    <!-- Datatables -->
    <link href="{{ url('vendor/datatables.net-bs/css/dataTables.bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('vendor/datatables.net-buttons-bs/css/buttons.bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('vendor/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('vendor/datatables.net-responsive-bs/css/responsive.bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('vendor/datatables.net-scroller-bs/css/scroller.bootstrap.min.css') }}" rel="stylesheet">

    <!-- jquery -->
    <script src="//ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <!-- Custom Theme Style -->

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
  <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link href="{{ url('public/gv/build/css/custom.min.css') }}" rel="stylesheet">
      <!-- Modern UI Overlay -->
    <link href="/css/modern-overlay.css" rel="stylesheet">
      <!-- <meta name="csrf-token" content="{{ csrf_token() }}" /> -->
  </head>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container">
        <div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <a href="index.html" class="site_title"><i class="fa fa-university"></i> <span>SICT!</span></a>
            </div>

            <div class="clearfix"></div>

            <!-- menu profile quick info -->
            <div class="profile clearfix">
              <div class="profile_pic">
                <img src="{{ url('public/gv/images/img.jpg') }}" alt="..." class="img-circle profile_img">
              </div>
              <div class="profile_info">
                <span>Welcome,</span>
                <a href="logout">Thoát</a>
              </div>
            </div>
            <!-- /menu profile quick info -->

            <br />

			 
	
	



	
	
	
	
	
	
	
	





            <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
                <h3>Hệ thống quản lý ĐBCLGD</h3>
                <ul class="nav side-menu">
                  
	
	
	
                  <li><a><i class="fa fa-users"></i>Hệ thống<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
						<li><a href="#">Năm làm việc</a></li>
                      <li><a href="#">Khoa Tổ bộ môn</a></li>
                      <li><a href="#">Chức vụ</a></li>
                      <li><a href="#">Tài khoản cán bộ</a></li>
                      <li><a href="#">Khai báo tham số hệ thống</a></li>
                    </ul>
                  </li>
					
                  <li><a><i class="fa fa-mortar-board"></i>Khai báo Thông tin <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
					
                      <li><a href="#">Danh mục viết tắt</a></li>
                      <li><a href="#">Lập quyết định tự đánh giá</a></li>
                      <li><a href="#">Kế hoạch Tự Đánh giá </a></li>
                      <li><a href="#">Danh sách nhóm công tác</a></li>
                      <li><a href="#">Danh sách hội đồng tự đánh giá</a></li>
                      <li><a href="#">Kế hoạch minh chứng của trường</a></li>
                      <li><a href="#">Phân công tự đánh giá</a></li>
					  </ul>
                  </li>  

					<li><a><i class="fa fa-mortar-board"></i>Viết báo cáo đánh giá <span class="fa fa-chevron-down"></span></a></li>	  
                </ul>
              </div>
			<?php
			   if (session()->get('emailadmin') != null){
			?>
              
			<?php
			}
			if (session()->get('emailkhaothi') != null){
			?>
              <div class="menu_section">
                <h3>Phòng Khảo thí & ĐBCL</h3>
                <ul class="nav side-menu">
                     <li><a><i class="fa fa-table"></i> Lớp học phần <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('khaothi.getDSLopHP'); ?>">Nhập điểm</a></li>           
                    </ul>
                  </li>
				    <li><a><i class="fa fa-institution"></i> Lớp Đồ án <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getDSLopHPDoAn'); ?>">Danh sách đồ án</a></li>
                      <li><a href="<?php echo route('ad.getDAKhongBaoVe'); ?>">Danh sách không được bảo vệ</a></li>
                      <li><a href="<?php echo route('ad.getDSDotBaoVe'); ?>">Danh sách hội đồng</a></li>
                      <li><a href="<?php echo route('ad.getDAKhongBaoVe'); ?>">Nhập điểm đồ án</a></li>
                    </ul>
                  </li>
				  
				   <li><a><i class="fa fa-table"></i> Quản lý thi <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="#">Quản lý đợt thi</a></li>           
                      <li><a href="#">Quản lý suất thi</a></li>           
                      <li><a href="#">Quản lý cán bộ coi thi</a></li>           
                    </ul>
                  </li>
				  
                </ul>
              </div>
			  
			<?php
			   }
			  if (session()->get('emailtv') != null){
			?>
              <div class="menu_section">
                <h3>Phòng Kế hoạch Tài chính</h3>
                <ul class="nav side-menu">
                     <li><a><i class="fa fa-table"></i> Học phí <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
                      <li><a href="<?php echo route('ad.getHPSV'); ?>">Nộp học phí</a></li>      
					  <li><a href="<?php echo route('ad.getBienLai'); ?>">Tra cứu biên lai</a></li>           					  
                      <li><a href="<?php echo route('ad.thongkeHPTrucTrac'); ?>">Rà soát HP và lớp HP</a></li>
					  <li><a href="<?php echo route('ad.getSuaHoaDon'); ?>">Thiết lập mã HP</a></li>
                    </ul>
                  </li>
				  
				  
				  <li><a><i class="fa fa-table"></i> Miễn giảm - Gia Hạn <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">          
                      <li><a href="<?php echo route('ad.getMienGiamHocPhi'); ?>">Miễn giảm</a></li>
					  <li><a href="<?php echo route('ad.getMienGiamGiaHan'); ?>">Gia hạn</a></li>
                    </ul>
                  </li>
				  
				  <li><a><i class="fa fa-table"></i> Thống kê <span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">          
                      <li><a href="<?php echo route('ad.getHPThongKe'); ?>">Thống kê học phí chung</a></li>
					  <li><a href="<?php echo route('ad.getHPThongKeGDQP'); ?>">Thống kê GDQP</a></li>
					  <li><a href="<?php echo route('ad.getHPThongKeGDTC'); ?>">Thống kê GDTC</a></li>
					  <li><a href="<?php echo route('ad.getHPThongKeBHYT'); ?>">Thống kê BHYT</a></li>
                      <!--<li><a href="/chunhiem/nohp">Danh sách nợ học phí</a></li>-->
                      <li><a href="<?php echo route('ad.thongkeNoHP'); ?>">Thống kê nợ học phí</a></li>
                      <li><a target="_blank" href="<?php echo route('ad.getGVCN'); ?>">Thống kê lớp sinh hoạt</a></li>
					   <li><a href="<?php echo route('ad.thongKeGioGiang'); ?>">Thống kê giờ giảng</a></li>
                    </ul>
                  </li>
                </ul>
              </div>
			  
			<?php
			   } 
			   if (session()->get('emailctsv') != null){
			?>
              <div class="menu_section">
                <h3>Phòng Công tác sinh viên</h3>
                <ul class="nav side-menu">
				
				<li><a><i class="fa fa-mortar-board"></i>Quản lý sinh viên<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
					
                      <li><a href="http://vku.udn.vn/nhaphoc2021">Quản lý sinh viên nhập học</a></li>
                      <li><a href="#">Quản lý sinh viên</a></li>
                      <li><a href="/admincp/hoc-phi/thongkeTuyenSinhRieng">Quản lý tuyển sinh riêng</a></li>
                      <li><a href="#">Quản lý cựu sinh viên</a></li>
					  </ul>
                  </li>                 
				  
				  
                   <li><a><i class="fa fa-mortar-board"></i>GVCN - Lớp sinh hoạt<span class="fa fa-chevron-down"></span></a>
                    <ul class="nav child_menu">
					
                      <li><a href="<?php echo route('ad.dslopsh'); ?>">GVCN</a></li>
                      <li><a href="<?php echo route('ad.themlopsh'); ?>">Thêm Lớp sinh hoạt</a></li>
                      <li><a target="_blank" href="<?php echo route('ad.getGVCN'); ?>">Lớp sinh hoạt</a></li>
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

              <div class="nav toggle">
                <a id="menu_toggle"><i class="fa fa-bars"></i></a>
              </div>

              <ul class="nav navbar-nav navbar-right">
                <li class="">
                  <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                    <img src="{{ url('public/gv/images/img.jpg') }}" alt="">Admin
                    <!-- <span class=" fa fa-angle-down"></span> -->
                  </a>
                  <!--
                  <ul class="dropdown-menu dropdown-usermenu pull-right">
                    <li><a href="javascript:;"> Profile</a></li>
                    <li>
                      <a href="javascript:;">
                        <span class="badge bg-red pull-right">50%</span>
                        <span>Settings</span>
                      </a>
                    </li>
                    <li><a href="javascript:;">Help</a></li>
                    <li><a href="login.html"><i class="fa fa-sign-out pull-right"></i> Log Out</a></li>
                  </ul>
                  -->
                </li>

                <li role="presentation" class="dropdown">
                  <!--
                  <a href="javascript:;" class="dropdown-toggle info-number" data-toggle="dropdown" aria-expanded="false">
                    <i class="fa fa-envelope-o"></i>
                    <span class="badge bg-green">6</span>
                  </a>
                  -->
                  <ul id="menu1" class="dropdown-menu list-unstyled msg_list" role="menu">
                    <li>
                      <a>
                        <span class="image"><img src="{{ url('public/gv/images/img.jpg') }}" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <a>
                        <span class="image"><img src="{{ url('public/gv/images/img.jpg') }}" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <a>
                        <span class="image"><img src="{{ url('public/gv/images/img.jpg') }}" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <a>
                        <span class="image"><img src="{{ url('public/gv/images/img.jpg') }}" alt="Profile Image" /></span>
                        <span>
                          <span>John Smith</span>
                          <span class="time">3 mins ago</span>
                        </span>
                        <span class="message">
                          Film festivals used to be do-or-die moments for movie makers. They were where...
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="text-center">
                        <a>
                          <strong>See All Alerts</strong>
                          <i class="fa fa-angle-right"></i>
                        </a>
                      </div>
                    </li>
                  </ul>
                </li>
              </ul>
            </nav>
          </div>
        </div>
        <!-- /top navigation -->

        <!-- page content -->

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
              ©Bản quyền thuộc về Đại học Đà Nẵng - <a href="http://vku.udn.vn">Trường Đại học Công nghệ Thông tin và Truyền thông Việt - Hàn</a>
            </div>
            <div class="clearfix"></div>
          </footer>
        <!-- /footer content -->
      </div>
    </div>

    <!-- jQuery -->
    <script src="{{ url('vendor/jquery/dist/jquery.min.js') }}"></script>
    <!-- Bootstrap -->
    <script src="{{ url('vendor/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <!-- FastClick -->
    <script src="{{ url('vendor/fastclick/lib/fastclick.js') }}"></script>
    <!-- NProgress -->
    <script src="{{ url('vendor/nprogress/nprogress.js') }}"></script>
    <!-- Chart.js -->
    <script src="{{ url('vendor/Chart.js/dist/Chart.min.js') }}"></script>
    <!-- gauge.js -->
    <script src="{{ url('vendor/gauge.js/dist/gauge.min.js') }}"></script>
    <!-- bootstrap-progressbar -->
    <script src="{{ url('vendor/bootstrap-progressbar/bootstrap-progressbar.min.js') }}"></script>
    <!-- iCheck -->
    <script src="{{ url('vendor/iCheck/icheck.min.js') }}"></script>
    <!-- Skycons -->
    <script src="{{ url('vendor/skycons/skycons.js') }}"></script>
    <!-- Flot -->
    <script src="{{ url('vendor/Flot/jquery.flot.js') }}"></script>
    <script src="{{ url('vendor/Flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ url('vendor/Flot/jquery.flot.time.js') }}"></script>
    <script src="{{ url('vendor/Flot/jquery.flot.stack.js') }}"></script>
    <script src="{{ url('vendor/Flot/jquery.flot.resize.js') }}"></script>
    <!-- Flot plugins -->
    <script src="{{ url('vendor/flot.orderbars/js/jquery.flot.orderBars.js') }}"></script>
    <script src="{{ url('vendor/flot-spline/js/jquery.flot.spline.min.js') }}"></script>
    <script src="{{ url('vendor/flot.curvedlines/curvedLines.js') }}"></script>
    <!-- DateJS -->
    <script src="{{ url('vendor/DateJS/build/date.js') }}"></script>
    <!-- JQVMap -->
    <script src="{{ url('vendor/jqvmap/dist/jquery.vmap.js') }}"></script>
    <script src="{{ url('vendor/jqvmap/dist/maps/jquery.vmap.world.js') }}"></script>
    <script src="{{ url('vendor/jqvmap/examples/js/jquery.vmap.sampledata.js') }}"></script>
    <!-- bootstrap-daterangepicker -->
    <script src="{{ url('vendor/moment/min/moment.min.js') }}"></script>
    <script src="{{ url('vendor/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
    <!-- Datatables -->
    <script src="{{ url('vendor/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-buttons-bs/js/buttons.bootstrap.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-buttons/js/buttons.flash.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-keytable/js/dataTables.keyTable.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-responsive-bs/js/responsive.bootstrap.js') }}"></script>
    <script src="{{ url('vendor/datatables.net-scroller/js/dataTables.scroller.min.js') }}"></script>
    <script src="{{ url('vendor/jszip/dist/jszip.min.js') }}"></script>
    <script src="{{ url('vendor/pdfmake/build/pdfmake.min.js') }}"></script>
    <script src="{{ url('vendor/pdfmake/build/vfs_fonts.js') }}"></script>
	
    <!-- Custom Theme Scripts -->
    <script src="{{ url('public/gv/build/js/custom.min.js') }}"></script>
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
				});
				$( "#alert" ).click(function() {
				  $( "#alert" ).remove();
				  $( ".modal-backdrop" ).remove();
				});
			});
			
		</script>
	<?php
		Session::put("flash_message", null);
	  }
	  ?>
  <div id="fb-root"></div>
      <script>
        window.fbAsyncInit = function() {
          FB.init({
            xfbml            : true,
            version          : 'v8.0'
          });
        };

        (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/vi_VN/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));</script>

      <!-- Your Chat Plugin code -->
      <div class="fb-customerchat"
        attribution=setup_tool
        page_id="386727651879763"
  logged_in_greeting="Phòng Đào tạo có thể giúp gì cho bạn. Nếu có bất cứ vấn đề gì hãy liên lạc để Phòng giải quyết ngay"
  logged_out_greeting="Phòng Đào tạo có thể giúp gì cho bạn. Nếu có bất cứ vấn đề gì hãy liên lạc để Phòng giải quyết ngay">
      </div>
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

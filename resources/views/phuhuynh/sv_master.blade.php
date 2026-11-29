<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Hệ thống phụ huynh VKU - Trường Đại học CNTT&TT Việt - Hàn</title>
	<?php
	//env('CDN_URL') = "<?php echo env('CDN_URL');?>/";
	?>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">   
    <!-- Bootstrap -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.3/css/font-awesome.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="<?php echo env('CDN_URL');?>/public/vendor/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="<?php echo env('CDN_URL');?>/public/vendor/iCheck/skins/flat/green.css" rel="stylesheet">
	
    <!-- bootstrap-progressbar -->
    <link href="<?php echo env('CDN_URL');?>/public/vendor/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
    <!-- JQVMap -->
    <link href="<?php echo env('CDN_URL');?>/public/vendor/jqvmap/dist/jqvmap.min.css" rel="stylesheet"/>
    <!-- bootstrap-daterangepicker -->
    <link href="<?php echo env('CDN_URL');?>/public/vendor/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <!-- Datatables -->
    <link href="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">

	
    <!-- jquery -->
    <script src="//ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <!-- Custom Theme Style -->
    <link href="<?php echo env('CDN_URL');?>/public/gv/build/css/custom.min.css" rel="stylesheet">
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
              <a href="/" class="site_title"><i class="fa fa-university"></i> <span>VKU!</span></a>
            </div>

            <div class="clearfix"></div>

            <!-- menu profile quick info -->
            <div class="profile clearfix">
              <div class="profile_pic">
                <img style="max-height:100px" src='<?php echo env('CDN_URL');?>/sinhvien/{!! $ttSv['masv']  !!}.jpg' alt="" class='img-circle profile_img'>
              </div>
              <div class="profile_info">
                <span>Xin chào,</span>
				<?php if ($ttSv != null){
					$dienthoai = "";
				$sv = json_decode(\App\Helpers\CacheHelper::getRaw('config/sinhvien_chitiet.json'));
				
				foreach ($sv as $s){

					if ($s->masv == $ttSv['masv']){
						$dienthoai = " ".$s->dienthoai." ".$s->dienthoaigiadinh;
						break;
					}
				}
				
				?>
                <h2 title="<?php echo session()->get("email").$dienthoai;?> ">{!! $ttSv['hodem'] !!} {!! $ttSv['ten']  !!}</h2>
				<?php }else{
					?>
						<meta http-equiv="refresh" content="2;url=/sv/" />

				<?php } ?>
              </div>
            </div>
            <!-- /menu profile quick info -->

            <br />

            <!-- sidebar menu -->
            <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
              <div class="menu_section">
               <?php
					$namhoc = DB::select("SELECT batdaunamhoc FROM table_namhoc_hocky WHERE hienhanh = 1");					
					
					$tuanbatdau = $namhoc[0]->batdaunamhoc;
					$ngaybatdau = strtotime($tuanbatdau);
					$khoangcach = time() - $ngaybatdau + 60*60*7;
					$tuanhientai = ceil(($khoangcach / (60 * 60 * 24)) / 7);
					
					
			  ?>
                <h3>TUẦN HỌC THỨ <?php echo $tuanhientai;?></h3>
                <ul class="nav side-menu">
                  
				    
                  <li title="<?php echo session()->get("email");?>" ><a href="/phuhuynh/<?php echo session()->get("masv");?>/<?php echo session()->get("cmnd");?>" ><i class="fa fa-street-view"></i>Thông tin chung</a></li>
                  
				 
                  
				  
				  
				  
                  
				
				 
					  <li><a href="<?php echo route('phuhuynh.hocphidanop', [session()->get("masv"), session()->get("cmnd")]); ?>" ><i class="fa fa-credit-card"></i>Học phí đã nộp</a></li>
					  <li><a href="<?php echo route('phuhuynh.hpsapnop', [session()->get("masv"), session()->get("cmnd")]); ?>" ><i class="fa fa-book"></i>Học phí sắp tới</a></li>
					
				 
				 
				  
                
                </ul>
              </div>
            </div>
            <!-- /sidebar menu -->
			<div class="sidebar-footer hidden-small">
              <a data-toggle="tooltip" data-placement="top" title="Tùy chỉnh">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="FullScreen" onclick="openFullscreen()" >
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" href="/sv/quanlylop" title="Nhập vai trò quản lý lớp">
                <span class="glyphicon glyphicon-user" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Thoát" href="/sv/logout">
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
                    <img src="<?php echo env('CDN_URL');?>/sinhvien/{!! $ttSv['masv']  !!}.jpg" alt="">{!! $ttSv['hodem'] !!} {!! $ttSv['ten']  !!} - {!! $ttSv['masv']  !!}
                    <!-- <span class=" fa fa-angle-down"></span> -->
                  </a>
                  
                  <ul class="dropdown-menu dropdown-usermenu pull-right">
                  
                    <li><a href="/sv/logout/"><i class="fa fa-sign-out pull-right"></i> Thoát</a></li>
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
              ©Bản quyền thuộc về <a href="//daotao.vku.udn.vn">Trường ĐH CNTT&TT Việt - Hàn</a> - Đại học Đà Nẵng
            </div>
            <div class="clearfix"></div>
          </footer>
        <!-- /footer content -->
      </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
    <!-- Bootstrap -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js"></script>
    <!-- FastClick -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/nprogress/nprogress.js"></script>
    <!-- Chart.js -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/Chart.js/dist/Chart.min.js"></script>
    <!-- gauge.js -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/gauge.js/dist/gauge.min.js"></script>
    <!-- bootstrap-progressbar -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
    <!-- iCheck -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/iCheck/icheck.min.js"></script>
    <!-- Skycons -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/skycons/skycons.js"></script>
    <!-- Flot -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/Flot/jquery.flot.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/Flot/jquery.flot.pie.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/Flot/jquery.flot.time.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/Flot/jquery.flot.stack.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/Flot/jquery.flot.resize.js"></script>
    <!-- Flot plugins -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/flot.orderbars/js/jquery.flot.orderBars.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/flot-spline/js/jquery.flot.spline.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/flot.curvedlines/curvedLines.js"></script>
    <!-- DateJS -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/DateJS/build/date.js"></script>
    <!-- JQVMap -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/jqvmap/dist/jquery.vmap.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/jqvmap/dist/maps/jquery.vmap.world.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <!-- bootstrap-daterangepicker -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/moment/min/moment.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/bootstrap-daterangepicker/daterangepicker.js"></script>
    <!-- Datatables -->
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/jszip/dist/jszip.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/pdfmake/build/pdfmake.min.js"></script>
    <script src="<?php echo env('CDN_URL');?>/public/vendor/pdfmake/build/vfs_fonts.js"></script>

    <!-- Custom Theme Scripts -->
    <script src="<?php echo env('CDN_URL');?>/public/gv/build/js/custom.min.js"></script>
	<!-- Load Facebook SDK for JavaScript -->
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

	<script src="https://code.jquery.com/jquery-1.11.1.min.js"></script>
 
<script src="https://code.jquery.com/ui/1.11.1/jquery-ui.min.js"></script>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.11.1/themes/smoothness/jquery-ui.css" />

		  <script type="text/javascript">
			
			$( document ).ready(function() {
				event.preventDefault();
				jQuery.noConflict();
				$('#alert').modal('show');
				$('#alert').attr('class', 'modal show fade in')
				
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
    
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-118234607-2"></script>
<script>
var elem = document.documentElement;
function openFullscreen() {
  if (elem.requestFullscreen) {
    elem.requestFullscreen();
  } else if (elem.webkitRequestFullscreen) { /* Safari */
    elem.webkitRequestFullscreen();
  } else if (elem.msRequestFullscreen) { /* IE11 */
    elem.msRequestFullscreen();
  }
}

  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-118234607-2');
</script>
	
  </body>
</html>

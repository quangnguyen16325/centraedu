<?php if (session()->get('is_center_sv')) { header('Location: /sv/center'); exit; } ?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@hasSection('title')@yield('title') - @endif{{ setting('app.school_name', 'Trường Công nghệ Thông tin và Truyền thông') }}</title>
	<?php
	//env('CDN_URL') = "https://daotao.vku.udn.vn/";
	?>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;700&display=swap" rel="stylesheet">   
    <!-- Bootstrap -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/v4-shims.min.css" rel="stylesheet">
    <!-- NProgress -->
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/nprogress/nprogress.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/iCheck/skins/flat/green.css" rel="stylesheet">
	
    <!-- bootstrap-progressbar -->
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/bootstrap-progressbar/css/bootstrap-progressbar-3.3.4.min.css" rel="stylesheet">
    <!-- JQVMap -->
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/jqvmap/dist/jqvmap.min.css" rel="stylesheet"/>
    <!-- bootstrap-daterangepicker -->
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
    <!-- Datatables -->
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/datatables.net-buttons-bs/css/buttons.bootstrap.min.css" rel="stylesheet">
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/datatables.net-fixedheader-bs/css/fixedHeader.bootstrap.min.css" rel="stylesheet">
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/datatables.net-responsive-bs/css/responsive.bootstrap.min.css" rel="stylesheet">
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/vendor/datatables.net-scroller-bs/css/scroller.bootstrap.min.css" rel="stylesheet">

	
    <!-- jquery -->
    <script src="//ajax.aspnetcdn.com/ajax/jQuery/jquery-3.2.1.min.js"></script>
    <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
    <!-- Custom Theme Style -->
    <link href="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/public/gv/build/css/custom.min.css" rel="stylesheet">
	{!! App\Controller\Admin\AutoController::svCanhbao() !!}
      <!-- Modern UI Overlay -->
    <link href="/css/modern-overlay.css" rel="stylesheet">
      <meta name="csrf-token" content="{{ csrf_token() }}" />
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
</style>
    <div class="container body">
      <div class="main_container">
        <div class="col-md-3 left_col">
          <div class="left_col scroll-view">
            <div class="navbar nav_title" style="border: 0;">
              <a href="/" class="site_title"><i class="fa fa-university"></i> <span>{{ setting('app.sidebar_brand', 'ERIPT!') }}</span></a>
            </div>

            <div class="clearfix"></div>

            <!-- menu profile quick info -->
            <div class="profile clearfix">
              <div class="profile_pic">
                @php
                  if (!isset($ttSv)) {
                      $__masv = session()->get('masv');
                      $__email = session()->get('email');
                      if ($__masv) {
                          $ttSv = (array) DB::table('table_sinhvien')->where('masv', $__masv)->first();
                      } elseif ($__email) {
                          $ttSv = (array) DB::table('table_sinhvien')->where('email', $__email)->first();
                      }
                  }
                @endphp
                @if(!empty($ttSv['avatar_url']))
                  <img style="max-height:100px" src="{{ $ttSv['avatar_url'] }}" alt="" class="img-circle profile_img" onerror="this.onerror=null;this.src='{{ asset('images/default_avatar.png') }}'">
                @elseif(!empty($ttSv['anhthe']))
                  <img style="max-height:100px" src="{{ $ttSv['anhthe'] }}" alt="" class="img-circle profile_img" onerror="this.onerror=null;this.src='{{ asset('images/default_avatar.png') }}'">
                @else
                  <img style="max-height:100px" src="{{ asset('images/default_avatar.png') }}" alt="" class="img-circle profile_img">
                @endif
              </div>
              <div class="profile_info">
                <span>Xin chào,</span>
				<?php if (!empty($ttSv)){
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
                @if(session('sv_nav_template') === 'demo1')
                  @include('sv.partials.sv_nav_demo1')
                @elseif(session('sv_nav_template') === 'demo2')
                  @include('sv.partials.sv_nav_demo2')
                @else
                <h3>TUẦN HỌC THỨ <?php echo $tuanhientai;?></h3>
                <ul class="nav side-menu">
                  
				    
                  <li title="<?php echo session()->get("email");?>" ><a href="#" ><i class="fa fa-street-view"></i>Lý lịch sinh viên</a>
					<ul class="nav child_menu">
							<li><a href="/sv/hoso" ><i class="fa fa-bar-chart"></i>Quản lý lý lịch</a> </li>
							<li><a href="/sv/tam-tru" ><i class="fa fa-user"></i>Khai báo tạm trú</a></li>
							
						</ul>
                  </li>
				  <?php if (session()->get("loptruong") != null){?>
				  <li title="<?php echo session()->get("email");?>" ><a href="#" ><i class="fa fa-bookmark"></i>Quản lý lớp sinh hoạt</a>
						<ul class="nav child_menu">
							<li><a href="<?php echo route('sv.hoplop.listhoplop'); ?>" ><i class="fa fa-bar-chart"></i>Biên bản họp lớp</a> </li>
							<li><a href="/sv/canbolop-danh-gia" ><i class="fa fa-user"></i>BCS đánh giá rèn luyện</a></li>
						</ul>
				   </li>
				   <?php } ?>
				  
				  <!--
				   <li title="<?php echo session()->get("email");?>" ><a href="#" ><i class="fa fa-bookmark"></i>Đăng ký chuyên ngành</a>
						<ul class="nav child_menu">
						
						<li><a href="<?php echo route('sv.dangkyKhaoSatChuyenNganh'); ?>" ><i class="fa fa-bar-chart"></i>Khảo sát đăng ký</a> </li>
							<li><a href="<?php echo route('sv.getdangkychuyennganh'); ?>" ><i class="fa fa-bookmark"></i>Đăng ký chuyên ngành</a> </li>
							<li><a href="<?php echo route('sv.getdangkychuyennganhGCP'); ?>" ><i class="fa fa-bookmark"></i>Đăng ký Chương Trình Đào tạo Toàn Câu</a> </li>
						</ul>
				   </li>
				   -->
				  <li><a href="#" ><i class="fa fa-plus-circle"></i>Đăng ký học</a>
				  <ul class="nav child_menu">
					  <li><a href="<?php echo route('sv.dangkyTinChi'); ?>" ><i class="fa fa-bookmark"></i>Đăng ký khối lượng</a></li>
					  <li><a href="<?php echo route('sv.dangkyKhaoSatHocGhep'); ?>" ><i class="fa fa-book"></i>Đăng ký học cải thiện</a></li>
					  <li><a href="<?php echo route('sv.dangkyKhaoSatMoLop'); ?>" ><i class="fa fa-book"></i>Khảo sát mở lớp</a></li>
					  <li><a href="<?php echo route('sv.phanluongdangky'); ?>" ><i class="fa fa-bookmark"></i>Phân luồng đăng ký</a></li>
					  <li><a href="<?php echo route('sv.getHocPhanConLai'); ?>" ><i class="fa fa-bookmark"></i>Tiến độ học tập</a></li>
					  <!--<li><a href="<?php echo route('sv.xacnhanhoc'); ?>" ><i class="fa fa-book"></i>Xác nhận khối lượng</a></li>-->
				  </ul>  
                  
                  </li>
				   <li><a href="#" ><i class="fa fa-calendar"></i>Thời khóa biểu</a>
				  <ul class="nav child_menu">
					 
                  <li><a href="<?php echo route('sv.getFullTKB'); ?>" ><i class="fa fa-clock-o"></i>Lịch học theo tuần</a>
                  <li><a href="<?php echo route('sv.getTKB'); ?>" ><i class="fa fa-calendar-o"></i>Lịch học chi tiết</a>
                  <li><a href="<?php echo route('sv.getTKBLichThi'); ?>" ><i class="fa fa-calendar-o"></i>Lịch thi</a>
                  <li><a href="<?php echo route('sv.getTKBToanKhoa'); ?>" ><i class="fa fa-calendar-o"></i>Thời khóa biểu toàn khóa</a>
				  
				  
				  </ul>
				  
                  </li>
				   <li><a href="#" ><i class="fa fa-inbox"></i>Lớp học phần</a>
				    <ul class="nav child_menu">
					 <li><a href="<?php echo route('sv.getLHP'); ?>" ><i class="fa fa-table"></i> Danh sách LHP</a></li>
					 <li><a href="<?php echo route('sv.exam.index'); ?>" ><i class="fa fa-file-text"></i> Bài kiểm tra</a></li>
					 <li><a href="<?php echo route('sv.examfinal.index'); ?>" ><i class="fa fa-graduation-cap"></i> Thi kết thúc</a></li>
                    </ul>
                  </li>
				  <li><a href="<?php echo route('sv.progress.index'); ?>" ><i class="fa fa-line-chart"></i>Tiến độ học tập</a>
                  </li>
				  
				  <li><a href="<?php echo route('sv.getlistDoAn'); ?>" ><i class="fa fa-calendar"></i>Lớp đồ án</a>
                  </li>
				  
				   <li><a href="#" ><i class="fa fa-phone"></i>Danh bạ điện thoại</a>
				    <ul class="nav child_menu">
                  <li><a href="<?php echo route('sv.getLienhe'); ?>" ><i class="fa fa-users"></i>Liên hệ Giảng viên</a></li>
                  <li><a href="<?php echo route('sv.getLienheSV'); ?>" ><i class="fa fa-phone"></i>Danh bạ sinh viên</a></li>
				  </ul>
				  </li>
				  <li><a href="#" ><i class="fa fa-print"></i>Kết quả học tập</a>
				    <ul class="nav child_menu">
					
					 <li><a href="<?php echo route('sv.getIndex'); ?>" ><i class="fa fa-bookmark"></i>Điểm học phần</a></li>
					 <li><a href="<?php echo route('sv.getKyhoc', ''); ?>" ><i class="fa fa-user"></i>Kết quả xét học vụ</a></li>
					 <li><a href="<?php echo route('sv.getChungChi', ''); ?>" ><i class="fa fa-user"></i>Chứng chỉ tốt nghiệp</a></li>
					</ul>
					</li>
					<li><a href="#" ><i class="fa fa-print"></i>Kết quả rèn luyện</a>
				    <ul class="nav child_menu">
						<li><a href="/sv/danh-gia" ><i class="fa fa-user"></i>SV tự đánh giá</a></li>
						<?php if (session()->get("loptruong") != null){?>
						<li><a href="/sv/canbolop-danh-gia" ><i class="fa fa-user"></i>Cán bộ lớp đánh giá</a></li>
						<?php } ?>
						<!--<li><a href="#" ><i class="fa fa-user"></i>Kết quả đánh giá</a></li>-->
					</ul>
					</li>
				  <li><a href="#" ><i class="fa fa-money"></i>Học phí</a>
				    <ul class="nav child_menu">
					
					  <li><a href="<?php echo route('sv.hocphidanop'); ?>" ><i class="fa fa-credit-card"></i>Học phí đã nộp</a></li>
					  <li><a href="<?php echo route('sv.hpsapnop'); ?>" ><i class="fa fa-book"></i>Học phí sắp tới</a></li>
					</ul>
					</li>
				  
				  <li><a href="#" ><i class="fa fa-commenting"></i>Khảo sát ý kiến</a>
				    <ul class="nav child_menu">
						<?php
						/*<li><a href="<?php echo route('sv.dangkyKhaoSatHocPhan'); ?>" ><i class="fa fa-university"></i>Đánh giá chương trình</a> </li>*/?>
						<!--<li><a href="<?php 
						//echo route('sv.dangkyKhaoSatMoLop'); 
						?>" ><i class="fa fa-folder-open-o"></i>Khảo sát mở lớp</a> </li>-->
						<li><a href="<?php echo route('sv.getIndex'); ?>" ><i class="fa fa-users"></i>Đánh giá lớp học phần</a> </li>
						<li><a href="<?php echo route('sv.getkhaosatvieclam'); ?>" ><i class="fa fa-table"></i>Khảo sát việc làm thêm</a> </li>
						<li><a href="/sv/khao-sat/lam-khao-sat/khao-sat-chat-luong-hoat-dong-phuc-vu-dao-tao" ><i class="fa fa-book"></i>Chất lượng phục vụ</a> </li>
						<li><a href="/sv/khao-sat/lam-khao-sat/khao-sat-thiet-bi-phuc-vu-hoc-tap" ><i class="fa fa-book"></i>Thiết bị phục vụ học</a> </li>
					</ul>
					</li>
					
				 
				  
                
                </ul>
                @endif
              </div>
            </div>
            <!-- /sidebar menu -->
			<div class="sidebar-footer hidden-small">
              <a data-toggle="tooltip" data-placement="top" title="Cập nhật lý lịch" href="/sv/hoso">
                <span class="glyphicon glyphicon-cog" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Toàn màn hình" href="javascript:void(0)" onclick="var e=document.documentElement;e.requestFullscreen?e.requestFullscreen():e.webkitRequestFullscreen?e.webkitRequestFullscreen():e.msRequestFullscreen&&e.msRequestFullscreen()">
                <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" href="/sv/hoso" title="Lý lịch sinh viên">
                <span class="glyphicon glyphicon-user" aria-hidden="true"></span>
              </a>
              <a data-toggle="tooltip" data-placement="top" title="Đăng xuất" href="/sv/logout">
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
                <li>
                  <a href="/sv/notification" style="position:relative" title="Thông báo">
                    <i class="fa fa-bell" style="font-size:16px"></i>
                    <span id="notif-badge" style="display:none; position:absolute; top:8px; right:4px; background:#dc2626; color:#fff; font-size:9px; padding:1px 5px; border-radius:10px; font-weight:700"></span>
                  </a>
                </li>
                <li class="">
                  <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                    @if(!empty($ttSv['anhthe']))
                      <img src="{{ $ttSv['anhthe'] }}" alt="">
                    @endif
                    @if(!empty($ttSv)){!! $ttSv['hodem'] !!} {!! $ttSv['ten']  !!} - {!! $ttSv['masv']  !!}@endif
                    <!-- <span class=" fa fa-angle-down"></span> -->
                  </a>
                  
                  <ul class="dropdown-menu dropdown-usermenu pull-right">
                  
                    <li><a href="/sv/logout/"><i class="fa fa-sign-out pull-right"></i> Thoát</a></li>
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
									 @foreach ($allnamhoc as $item)
                                    @if (in_array($item->id, $array))
                                        @continue
                                    @endif
									<?php
									$array[] = $item->id;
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
								  </select>
								</div>
							</div>
							
							<div class="col-xs-3 nopadding-left">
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
              {{ setting('app.footer_text', '©Bản quyền thuộc về Trường Công nghệ Thông tin và Truyền thông') }}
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
    <script src="https://daotao.vku.udn.vn/vendor/fastclick/lib/fastclick.js"></script>
    <!-- NProgress -->
    <script src="https://daotao.vku.udn.vn/vendor/nprogress/nprogress.js"></script>
    <!-- Chart.js -->
    <script src="https://daotao.vku.udn.vn/vendor/Chart.js/dist/Chart.min.js"></script>
    <!-- gauge.js -->
    <script src="https://daotao.vku.udn.vn/vendor/gauge.js/dist/gauge.min.js"></script>
    <!-- bootstrap-progressbar -->
    <script src="https://daotao.vku.udn.vn/vendor/bootstrap-progressbar/bootstrap-progressbar.min.js"></script>
    <!-- iCheck -->
    <script src="https://daotao.vku.udn.vn/vendor/iCheck/icheck.min.js"></script>
    <!-- Skycons -->
    <script src="https://daotao.vku.udn.vn/vendor/skycons/skycons.js"></script>
    <!-- Flot -->
    <script src="https://daotao.vku.udn.vn/vendor/Flot/jquery.flot.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/Flot/jquery.flot.pie.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/Flot/jquery.flot.time.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/Flot/jquery.flot.stack.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/Flot/jquery.flot.resize.js"></script>
    <!-- Flot plugins -->
    <script src="https://daotao.vku.udn.vn/vendor/flot.orderbars/js/jquery.flot.orderBars.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/flot-spline/js/jquery.flot.spline.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/flot.curvedlines/curvedLines.js"></script>
    <!-- DateJS -->
    <script src="https://daotao.vku.udn.vn/vendor/DateJS/build/date.js"></script>
    <!-- JQVMap -->
    <script src="https://daotao.vku.udn.vn/vendor/jqvmap/dist/jquery.vmap.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/jqvmap/dist/maps/jquery.vmap.world.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/jqvmap/examples/js/jquery.vmap.sampledata.js"></script>
    <!-- bootstrap-daterangepicker -->
    <script src="https://daotao.vku.udn.vn/vendor/moment/min/moment.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/bootstrap-daterangepicker/daterangepicker.js"></script>
    <!-- Datatables -->
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-buttons-bs/js/buttons.bootstrap.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-buttons/js/buttons.flash.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-buttons/js/buttons.html5.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-buttons/js/buttons.print.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-fixedheader/js/dataTables.fixedHeader.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-keytable/js/dataTables.keyTable.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-responsive-bs/js/responsive.bootstrap.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/datatables.net-scroller/js/dataTables.scroller.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/jszip/dist/jszip.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/pdfmake/build/pdfmake.min.js"></script>
    <script src="https://daotao.vku.udn.vn/vendor/pdfmake/build/vfs_fonts.js"></script>

    <!-- Custom Theme Scripts -->
    <script src="{{ setting('app.url', 'https://daotao.vku.udn.vn') }}/public/gv/build/js/custom.min.js"></script>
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
<script async src="https://www.googletagmanager.com/gtag/js?id={{ setting('app.google_analytics_id') }}"></script>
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

  gtag('config', '{{ setting("app.google_analytics_id") }}');
</script>
	
  <script>
  // Notification bell badge
  (function(){
    function checkNotifs(){
      $.getJSON('/sv/notification/unread-count', function(d){
        var b = document.getElementById('notif-badge');
        if(b && d.count > 0){ b.textContent = d.count > 9 ? '9+' : d.count; b.style.display = 'inline-block'; }
        else if(b){ b.style.display = 'none'; }
      });
    }
    checkNotifs();
    setInterval(checkNotifs, 30000);
  })();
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
            var heading = $('.page-title, h1:not(.logo-text), h2.title, h3.title').first(); // Adjusting for SV dashboard usually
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

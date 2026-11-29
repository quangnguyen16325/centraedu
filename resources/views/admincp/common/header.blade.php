<?php global $head; 

$_SERVER['HTTP_HOST'] = "daotao.sict.udn.vn";
$_SERVER['SERVER_NAME'] = "daotao.sict.udn.vn";
$_SERVER['SERVER_ADDR'] = "daotao.sict.udn.vn";
?>
<!DOCTYPE html> 
	<head>	
		
		<title>@yield('pageTitle') - Khoa Công nghệ Thông tin & Truyền thông - Đại học Đà Nẵng</title> 
		
		<meta http-equiv="content-type" content="text/html; charset=utf-8" /> 
		<meta name="robots" content="index,follow" /> 
		
		<meta http-equiv="content-language" content="vi"/>         
		<meta http-equiv="Content-Script-Type" content="text/javascript" /> 
		<meta http-equiv="Content-Style-Type" content="text/css" />	
		<meta name="description" content="<?php echo $head['HEADER_DESCRIPTION'] ?>" /> 
		<meta name="keywords" content="<?php echo $head['HEADER_KEYWORD'] ?>" /> 			
		<meta name="abstract" content="<?php echo $head['HEADER_ABSOLUTE'] ?>" />
		<meta name="google-site-verification" content="oiI1qVQx9lpU-bSMu_Z_q5B3Ap2b0aimEVmLklQJM1U" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta name="distribution" content="Global" /> 
		
		<meta name="REVISIT-AFTER" content="1 DAYS" /> 
		<meta name="RATING" content="GENERAL" /> 		
		
		<meta property="fb:app_id" content="834430776605346" />
		<meta property="fb:admins" content="100000297162906"/>
		
		
		<meta property="og:locale" content="vi_VN" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="<?php echo $head['HEADER_TITLE'] ?>" />
		<meta property="og:description" content="<?php echo $head['HEADER_DESCRIPTION'] ?>" />
		<meta property="og:site_name" content="<?php echo $head['HEADER_TITLE'] ?>" />
		<meta property='og:image' content='<?php echo $head['HEADER_IMAGE'] ?>'>
		
		
		
		<link rel="stylesheet" type="text/css" href="<?php echo DATA_URL;?>css/bootstrap.css" /> 
		<link rel="stylesheet" type="text/css" href="<?php echo DATA_URL;?>css/style.css" /> 
		
		
		<link rel="apple-touch-icon" sizes="180x180" href="<?php echo DATA_URL;?>/apple-touch-icon.png">
		<link rel="icon" type="image/png" href="<?php echo DATA_URL;?>/favicon-32x32.png" sizes="32x32">
		<link rel="icon" type="image/png" href="<?php echo DATA_URL;?>/favicon-16x16.png" sizes="16x16">
		<link rel="manifest" href="<?php echo DATA_URL;?>/manifest.json">
		<link rel="mask-icon" href="<?php echo DATA_URL;?>/safari-pinned-tab.svg" color="#5bbad5">
		<meta name="theme-color" content="#ffffff">
		
		
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/modernizr-2.6.2.js"></script>
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/jquery-2.1.1.js"></script>
		
		
		<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.4/js/bootstrap.min.js"></script>
		
		
		
		<link rel="stylesheet" type="text/css" href="<?php echo DATA_URL;?>css/jquery.alerts.css"  media="screen" /> 				
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/jquery.alerts.js"></script> 
		
		
		
		
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/jquery.queryloader2.js"></script>

		
			
		<link rel="stylesheet" type="text/css" href="<?php echo DATA_URL;?>js/highslide/highslide.css" />
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/highslide/highslide-with-gallery.js"></script>
		<link rel="stylesheet" type="text/css" href="<?php echo DATA_URL;?>css/jquery.fancybox-1.3.4.css" media="screen" />
		
		
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/cit.js"></script>
		
		<script type="text/javascript" src="<?php echo DATA_URL;?>js/bootstrap.youtubepopup.min.js"></script>
		<script>
		$(function () {
			$("a.youtube").YouTubeModal({ autoplay: 0, width:1000, draggable: true });
		});
		</script>

		<script>
			var BASE_URL = "<?php echo BASE_URL;?>";
			var DATA_URL = "<?php echo DATA_URL;?>";
		</script>
		<?php echo $head['HEADER_JS'] ?>
		<?php require_once (VIEWS_COMMON_PATH . "Session.tpl");?>
		
		</head> 
	<body>
	
<div class="banner">

	
    <div class="container visible-lg visible-md">
	    <div class="row" style="margin-bottom:5px; margin-top:5px">
	        <div class="col-md-7">
	        	<a href="<?php echo BASE_URL;?>"><img title="CIT" alt="CIT" style="width: 100%" src='<?php echo BASE_URL;?>images/banner.png' /></a>
	        </div>
	        <div class="col-md-5">

		        <div style="text-align:right">
					<?php
					if (Session::get('lang') == "en"){
					?>
			        <a style="text-decoration:none" href="#" title="Tiếng Việt"><img style="margin-top:-2px" src="<?php echo BASE_URL;?>images/vn.png" alt=""> Vietnamese</a>
					<?php
					}else{
					?>
			        <a style="text-decoration:none" href="#" title="English"><img style="margin-top:-2px" src="<?php echo BASE_URL;?>images/english.png" alt=""> English</a>
					<?php
					}
					?>
					
		        </div>
	        </div>
	    </div>
		<!--<div class="logo_bottom"></div>-->
    </div>
    <div class="container visible-sm visible-xs">
        <a href="<?php echo BASE_URL;?>" title="SICT">
		    <img title="SICT" alt="SICT" style="width: 100%" src='<?php echo BASE_URL;?>images/banner_mobile.png' />
        </a>											
    </div>
</div>



<nav id="top-navigator" class="navbar navbar-default " role="navigation">
    <div class="container" style="padding-left:0px;">
        <div class="navbar-header">

		<div class="hidden-lg hidden-md" style="position:absolute; top:15px; left:20px; width:100%;">
				<?php if (Session::get('lang') == "en"){ ?>
			        <a href="#" title="Tiếng Việt"><img style="margin-top:-2px;" src="<?php echo BASE_URL;?>images/vn.png" alt=""> Tiếng Việt</a>
				</div>
				<?php }else { ?>
			        <a href="#" title="English"><img style="margin-top:-2px;" src="<?php echo BASE_URL;?>images/english.png" alt=""> English</a>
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
			
				<?php require_once (VIEWS_COMMON_PATH . "header_navi.tpl");?>
                <form action="http://www.google.com/search" method="get" id="search" name="frmsearch">
				<fieldset class="form-search">
					<div class="input">
						<span>       
						<span class="searchInputContainer" style="width: 85%" data-moreresults="Xem thêm" data-noresult="Không tìm thấy kết quả">
							<input type="text" maxlength="255" size="20" name="query" id="search" class="txt-search" autocomplete="off" placeholder="<?php echo lang("Tìm kiếm...", "Search...");?>" style="width:90%;">
							<a style="display: inline !important; right: 0px !important"></a>
						</span>
							<input type="hidden" name="sitesearch" value="<?php echo BASE_URL;?>" />
							<input type="hidden" name="domains" value="<?php echo BASE_URL;?>" />
						<a  class="btn-search" href="#"><?php echo lang("Tìm kiếm thông tin", "Search");?></a>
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
	<br/>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</title>

    <!-- Bootstrap -->
    <link href="{{ url('vendor/bootstrap/dist/css/bootstrap.min.css') }}" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="{{ url('vendor/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet">
    <!-- NProgress -->
    <link href="{{ url('vendor/nprogress/nprogress.css') }}" rel="stylesheet">
    <!-- Animate.css -->
    <link href="{{ url('vendor/animate.css/animate.min.css') }}" rel="stylesheet">

    <!-- Custom Theme Style -->
    <link href="{{ url('public/gv/build/css/custom.min.css') }}" rel="stylesheet">
	<style>
	.btn2 {
		font-weight:bold;
		font-size:18px;
	}
	</style>
</head>

<body class="login">
<div>
    <a class="hiddenanchor" id="signup"></a>
    <a class="hiddenanchor" id="signin"></a>

    <div class="login_wrapper">
        <div class="animate form login_form">
            <section class="login_content">
                <form action="{{ route('gv.getLogin') }}" method="POST">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <h1>Nhóm giảng viên</h1>
					<!-- Latest compiled and minified CSS -->

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
				
					<div id="exTab1" class="container">	
						<ul  class="nav nav-pills">
							<li class="active"><a href="#2a" data-toggle="tab">Đăng Nhập</a>
							</li>
							
						</ul>
<br/>
						<div class="tab-content clearfix">
					
							<div class="tab-pane active" id="2a">
					  
					  
                    <div>
                        <input type="text" class="form-control" placeholder="Username" name="username" required="" />
                    </div>
                    <div>
                        <input type="password" class="form-control" placeholder="Password" name="password" required="" />
                    </div>
                    <div>
					
                        <button class="btn btn-default submit">Đăng nhập</button>
						
							</div>
					
						</div>
						  </div>

						  
						  
                    </div>


                    <div class="clearfix"></div>

                    <div class="separator">
                        <p class="change_link">Đến Trang chủ
                            <a href="http://vku.udn.vn" class="to_register"> TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN </a>
                        </p>

                        <div class="clearfix"></div>
                        <br />

                        <div>
                            <h1><i class="fa fa-university"></i> VKU!</h1>
                            <p>©2017-2021 Bản quyền thuộc về Trường Đại học Công nghệ Thông tin và Truyền thông Việt - Hàn, Đại học Đà Nẵng</p>
                        </div>
                    </div>
                </form>
            </section>
        </div>


    </div>
</div>
</body>
</html>

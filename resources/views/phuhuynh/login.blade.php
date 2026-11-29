<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>{{ setting('app.page_title', 'Hệ thống quản lý đào tạo') }} - Cổng Phụ huynh</title>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<style>
		* { margin: 0; padding: 0; box-sizing: border-box; }
		body {
			font-family: 'Inter', sans-serif;
			min-height: 100vh;
			background: linear-gradient(135deg, #ffffff 0%, #283593 100%);
			display: flex;
			align-items: center;
			justify-content: center;
		}
		.login-container {
			display: flex;
			width: 900px;
			max-width: 95vw;
			min-height: 520px;
			border-radius: 20px;
			overflow: hidden;
			box-shadow: 0 25px 60px rgba(0,0,0,0.15);
		}
		.login-hero {
			flex: 1;
			background: linear-gradient(135deg, #1a237e 0%, #283593 50%, #1565c0 100%);
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			padding: 40px;
			color: #fff;
			position: relative;
			overflow: hidden;
		}
		.login-hero::before {
			content: '';
			position: absolute;
			top: -50%;
			left: -50%;
			width: 200%;
			height: 200%;
			background: radial-gradient(circle, rgba(255,255,255,0.05) 0%, transparent 70%);
			animation: heroShimmer 8s ease-in-out infinite;
		}
		@keyframes heroShimmer {
			0%, 100% { transform: translate(0, 0); }
			50% { transform: translate(5%, 5%); }
		}
		.login-hero img { width: 120px; margin-bottom: 20px; border-radius: 12px; position: relative; z-index: 1; }
		.login-hero h2 {
			font-size: 26px; font-weight: 700; margin-bottom: 8px;
			text-shadow: 0 2px 8px rgba(0,0,0,0.3); position: relative; z-index: 1;
			text-align: center;
		}
		.login-hero p {
			font-size: 14px; opacity: 0.85; position: relative; z-index: 1;
			text-align: center; max-width: 280px; line-height: 1.6;
		}
		.shield-icon {
			font-size: 48px; margin-bottom: 16px; position: relative; z-index: 1;
			opacity: 0.9;
		}
		.login-form-panel {
			flex: 1;
			background: #fff;
			padding: 48px 40px;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}
		.login-form-panel h3 {
			font-size: 24px; font-weight: 700; color: #1a237e; margin-bottom: 4px;
		}
		.login-form-panel .subtitle {
			font-size: 14px; color: #666; margin-bottom: 28px;
		}
		.form-group { margin-bottom: 18px; }
		.form-group label {
			display: block; font-size: 13px; font-weight: 600; color: #333;
			margin-bottom: 6px;
		}
		.form-group input[type="text"],
		.form-group input[type="password"] {
			width: 100%; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 10px;
			font-size: 14px; font-family: 'Inter', sans-serif; color: #333;
			transition: border-color 0.3s, box-shadow 0.3s; outline: none;
			background: #fafafa;
		}
		.form-group input:focus {
			border-color: #283593; box-shadow: 0 0 0 3px rgba(40,53,147,0.1);
			background: #fff;
		}
		.captcha-row {
			display: flex; align-items: center; gap: 12px;
		}
		.captcha-row input { flex: 1; }
		.captcha-row img {
			height: 48px; border-radius: 8px; border: 2px solid #e0e0e0;
			cursor: pointer;
		}
		.btn-login {
			width: 100%; padding: 14px; border: none; border-radius: 10px;
			background: linear-gradient(135deg, #1a237e, #283593);
			color: #fff; font-size: 16px; font-weight: 600; cursor: pointer;
			transition: transform 0.2s, box-shadow 0.2s; font-family: 'Inter', sans-serif;
			margin-top: 8px;
		}
		.btn-login:hover {
			transform: translateY(-2px);
			box-shadow: 0 8px 24px rgba(26,35,126,0.3);
		}
		.btn-login:active { transform: translateY(0); }
		.alert-error {
			background: #fff3f3; border: 1px solid #ffcdd2; border-radius: 10px;
			padding: 12px 16px; color: #c62828; font-size: 13px; margin-bottom: 16px;
			display: flex; align-items: center; gap: 8px;
		}
		.alert-error .fa { font-size: 16px; }
		.security-note {
			margin-top: 20px; padding: 14px 16px; background: #f3f5ff;
			border-radius: 10px; border-left: 4px solid #283593;
		}
		.security-note h5 {
			font-size: 13px; font-weight: 600; color: #1a237e; margin-bottom: 4px;
		}
		.security-note p {
			font-size: 12px; color: #555; margin: 0; line-height: 1.5;
		}
		.footer-text {
			text-align: center; margin-top: 24px; font-size: 12px; color: #999;
		}
		.footer-text a { color: #283593; text-decoration: none; }
		@media (max-width: 768px) {
			body { padding: 16px; }
			.login-container { flex-direction: column; min-height: auto; }
			.login-hero { padding: 32px 24px; }
			.login-hero h2 { font-size: 20px; }
			.login-form-panel { padding: 32px 24px; }
			.captcha-row { flex-direction: column; }
			.captcha-row img { width: 100%; height: auto; }
		}
	</style>
</head>

<body>
	<div>
		<div class="login-container">
			{{-- LEFT: Hero Panel --}}
			<div class="login-hero">
				<img src="{{ setting('app.logo_url') }}" alt="Logo" onerror="this.style.display='none'" />
				<div class="shield-icon"><i class="fa fa-shield"></i></div>
				<h2>Cổng Phụ huynh</h2>
				<p>{{ setting('app.page_title', 'Hệ thống quản lý đào tạo') }}</p>
				<p style="margin-top:12px; font-size:12px; opacity:0.7">
					Xem điểm, học phí và tiến độ học tập của con em
				</p>
			</div>

			{{-- RIGHT: Login Form --}}
			<div class="login-form-panel">
				<h3>Đăng nhập</h3>
				<p class="subtitle">Phụ huynh nhập thông tin để xem kết quả học tập</p>

				@if(session()->get('message') != "")
					<div class="alert-error">
						<i class="fa fa-exclamation-circle"></i>
						{{ session()->get('message') }}
					</div>
				@endif

				<form action="" method="post">
					@csrf
					<div class="form-group">
						<label for="masv"><i class="fa fa-graduation-cap"></i> Mã sinh viên:</label>
						<input type="text" id="masv" name="masv" placeholder="Nhập mã sinh viên" required autocomplete="off">
					</div>
					<div class="form-group">
						<label for="cmnd"><i class="fa fa-id-card"></i> CMND/CCCD của sinh viên:</label>
						<input type="password" id="cmnd" name="cmnd" placeholder="Nhập CMND hoặc CCCD" required>
					</div>
					<div class="form-group">
						<label for="capchar"><i class="fa fa-lock"></i> Mã bảo mật:</label>
						<div class="captcha-row">
							<input type="text" id="capchar" name="capchar" placeholder="Nhập mã bên cạnh" required autocomplete="off">
							<img src="/code" alt="Mã bảo mật" title="Nhấn để đổi mã" onclick="this.src='/code?'+Math.random()" />
						</div>
					</div>

					<button type="submit" class="btn-login">
						<i class="fa fa-sign-in"></i> Đăng nhập
					</button>
				</form>

				<div class="security-note">
					<h5><i class="fa fa-shield"></i> Bảo mật thông tin</h5>
					<p>
						Thông tin cá nhân của sinh viên được bảo mật theo quy định. 
						Phụ huynh cần sử dụng đúng mã sinh viên và số CMND/CCCD được đăng ký tại trường để truy cập.
						Vui lòng không chia sẻ thông tin đăng nhập cho người khác.
					</p>
				</div>

				<p class="footer-text">
					Cần hỗ trợ? Liên hệ Phòng Đào tạo: <a href="tel:02367337113">0236.733.7113</a>
				</p>
			</div>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
</body>
</html>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Hệ thống đào tạo</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%); }
        .login-card { background: #fff; border-radius: 16px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 25px 50px rgba(0,0,0,0.25); }
        .login-card h1 { font-size: 22px; font-weight: 700; color: #1e293b; margin-bottom: 4px; }
        .login-card .sub { font-size: 13px; color: #94a3b8; margin-bottom: 24px; }
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 500; color: #475569; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 10px 14px; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: border 0.2s; outline: none; }
        .form-group input:focus { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.1); }
        .btn-primary { width: 100%; padding: 12px; background: linear-gradient(135deg, #3b82f6, #2563eb); color: #fff; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; transition: transform 0.1s; }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,0.4); }
        .error { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 10px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .links { margin-top: 16px; text-align: center; font-size: 13px; }
        .links a { color: #3b82f6; text-decoration: none; }
        .links a:hover { text-decoration: underline; }
        .divider { text-align: center; margin: 20px 0; color: #94a3b8; font-size: 12px; position: relative; }
        .divider::before, .divider::after { content: ''; position: absolute; top: 50%; width: 40%; height: 1px; background: #e2e8f0; }
        .divider::before { left: 0; }
        .divider::after { right: 0; }
        .btn-google { width: 100%; padding: 10px; background: #fff; border: 1.5px solid #e2e8f0; border-radius: 8px; font-size: 13px; font-weight: 500; cursor: pointer; color: #475569; display: flex; align-items: center; justify-content: center; gap: 8px; transition: background 0.2s; }
        .btn-google:hover { background: #f8fafc; }
        .logo { text-align: center; margin-bottom: 20px; }
        .logo img { height: 48px; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo">
            <h1>🎓 Hệ thống Đào tạo</h1>
            <p class="sub">Đăng nhập bằng email hoặc mã sinh viên</p>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $e)
                    {{ $e }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ url('/sv/auth/login') }}">
            @csrf
            <div class="form-group">
                <label>Email / Mã sinh viên</label>
                <input type="text" name="email" value="{{ old('email') }}" placeholder="VD: email@vku.udn.vn hoặc 21GIT001" required autofocus>
            </div>
            <div class="form-group">
                <label for="sv-auth-login-password">Mật khẩu</label>
                <x-password-input id="sv-auth-login-password" />
            </div>
            <button type="submit" class="btn-primary">Đăng nhập</button>
        </form>
        <div style="margin-top:14px; padding-top:14px; border-top:1px dashed #e2e8f0">
            <p style="margin:0 0 8px; font-size:10px; font-weight:600; color:#94a3b8; text-transform:uppercase; letter-spacing:1px; text-align:center">⚡ Quick Login</p>
            <button type="button" onclick="document.querySelector('input[name=email]').value='17IT011'; document.querySelector('input[name=password]').value='123456';"
                style="width:100%; padding:10px 8px; background:linear-gradient(135deg,#7c3aed,#8b5cf6); border:none; border-radius:10px; font-size:11px; font-weight:600; cursor:pointer; color:#fff; font-family:Inter,sans-serif; transition:all .2s; text-align:center; box-shadow:0 2px 8px rgba(124,58,237,0.25)"
                onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 12px rgba(124,58,237,0.35)'" onmouseout="this.style.transform='';this.style.boxShadow='0 2px 8px rgba(124,58,237,0.25)'">
                🏫 HV Trung tâm · <span style="font-size:9px; opacity:.8">17IT011 / 123456</span>
            </button>
        </div>

        <div class="links">
            <a href="{{ url('/sv/auth/forgot') }}">Quên mật khẩu?</a>
        </div>
        <div class="divider">hoặc</div>

        <a href="{{ url('/login/google') }}" style="text-decoration:none">
            <button type="button" class="btn-google">
                <svg width="18" height="18" viewBox="0 0 48 48"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>
                Đăng nhập bằng Google
            </button>
        </a>

        <div class="links" style="margin-top:12px">
            <a href="{{ url('/sv') }}">← Quay lại trang chủ SV</a>
        </div>
    </div>
</body>
</html>

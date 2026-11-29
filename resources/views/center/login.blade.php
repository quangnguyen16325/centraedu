@extends('center.frontend_master')
@section('title', 'Đăng nhập — Centra Edu')
@section('content')
<style>
.ce-fe-login-wrap {
    min-height: calc(100vh - 140px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
    background: #F8FAFC;
}
.ce-fe-login-card {
    width: 100%;
    max-width: 960px;
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    background: #FFFFFF;
    border-radius: 20px;
    overflow: hidden;
    border: 1px solid #E2E8F0;
    box-shadow: 0 20px 50px -20px rgba(15, 23, 42, 0.16);
}
.ce-fe-login-visual {
    position: relative;
    min-height: 520px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 36px;
    color: #FFFFFF;
    background: #0F172A;
}
.ce-fe-login-visual img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.ce-fe-login-visual::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 23, 42, 0.12) 0%, rgba(15, 23, 42, 0.72) 72%, rgba(15, 23, 42, 0.92) 100%);
}
.ce-fe-login-visual__body {
    position: relative;
    z-index: 2;
}
.ce-fe-login-visual__badge {
    display: inline-block;
    padding: 5px 12px;
    border-radius: 999px;
    background: rgba(37, 99, 235, 0.30);
    border: 1px solid rgba(147, 197, 253, 0.40);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    margin-bottom: 12px;
}
.ce-fe-login-visual__title {
    margin: 0 0 8px;
    font-size: 26px;
    font-weight: 800;
    line-height: 1.25;
}
.ce-fe-login-visual__desc {
    margin: 0;
    font-size: 14px;
    line-height: 1.55;
    color: rgba(241, 245, 249, 0.88);
}
.ce-fe-login-form {
    padding: 44px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.ce-fe-login-form h1 {
    margin: 0 0 6px;
    font-size: 24px;
    font-weight: 800;
    color: #0F172A;
    letter-spacing: -0.02em;
}
.ce-fe-login-form__sub {
    margin: 0 0 24px;
    font-size: 14px;
    color: #64748B;
}
.ce-fe-field {
    margin-bottom: 16px;
}
.ce-fe-field label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 6px;
}
.ce-fe-input {
    width: 100%;
    height: 46px;
    border: 1.5px solid #CBD5E1;
    border-radius: 10px;
    padding: 0 14px;
    font-size: 14px;
    background: #F8FAFC;
    color: #0F172A;
    transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
}
.ce-fe-input:focus {
    background: #FFFFFF;
    border-color: #2563EB;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    outline: 2px solid transparent;
}
.ce-fe-input:focus-visible {
    outline: 2px solid #2563EB;
    outline-offset: 1px;
}
.ce-fe-input:is(:autofill, :-webkit-autofill) {
    border-color: #2563EB;
    box-shadow: inset 0 0 0 2px rgba(37, 99, 235, 0.25), inset 0 0 0 100vmax #EFF6FF;
    -webkit-text-fill-color: #0F172A;
    caret-color: #0F172A;
}
.ce-fe-submit {
    width: 100%;
    height: 48px;
    margin-top: 6px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 100%);
    color: #FFFFFF;
    font-size: 15px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 6px 18px -4px rgba(30, 58, 138, 0.45);
    transition: filter 0.16s ease, transform 0.16s ease;
}
.ce-fe-submit:hover {
    filter: brightness(1.06);
    transform: translateY(-1px);
}
@media (max-width: 820px) {
    .ce-fe-login-card {
        grid-template-columns: 1fr;
        max-width: 440px;
    }
    .ce-fe-login-visual {
        display: none;
    }
    .ce-fe-login-form {
        padding: 32px 24px;
    }
}
</style>
<div class="ce-fe-login-wrap">
    <div class="ce-fe-login-card">
        <div class="ce-fe-login-visual">
            <img src="{{ asset('images/centra/bg-login-student.webp') }}?v=3" alt="Không gian học tập Centra Edu" fetchpriority="high" decoding="async">
            <div class="ce-fe-login-visual__body">
                <span class="ce-fe-login-visual__badge">Centra Edu Smart Learning</span>
                <h2 class="ce-fe-login-visual__title">Bứt phá tiếng Nhật cùng lộ trình thông minh</h2>
                <p class="ce-fe-login-visual__desc">Đăng nhập để tiếp tục các khóa học JLPT N5–N2, tài liệu lớp học và bài luyện tập cá nhân hóa của bạn.</p>
            </div>
        </div>
        <div class="ce-fe-login-form">
            <h1>Đăng nhập</h1>
            <p class="ce-fe-login-form__sub">Chào mừng bạn quay trở lại Centra Edu.</p>

            @if($errors->any())
            <div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:10px;padding:12px 14px;margin-bottom:18px;font-size:13px;color:#B91C1C" role="alert">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
            @endif
            @if(session('flash_message'))
            <div style="background:#ECFDF5;border:1px solid #A7F3D0;border-radius:10px;padding:12px 14px;margin-bottom:18px;font-size:13px;color:#047857" role="status">
                {{ session('flash_message') }}
            </div>
            @endif

            <form method="POST" action="{{ ($is_center_domain ?? false) ? '/dang-nhap' : '/center/dang-nhap' }}">
                @csrf
                <div class="ce-fe-field">
                    <label for="center-login-email">Email</label>
                    <input id="center-login-email" class="ce-fe-input" type="email" name="email" value="{{ old('email') }}"
                           autocomplete="username" spellcheck="false" enterkeyhint="next" required autofocus
                           placeholder="hv.demo@centra-edu.vn">
                </div>
                <div class="ce-fe-field">
                    <label for="center-login-password">Mật khẩu</label>
                    <input id="center-login-password" class="ce-fe-input" type="password" name="password"
                           autocomplete="current-password" enterkeyhint="done" required
                           placeholder="Nhập mật khẩu">
                </div>
                <button type="submit" class="ce-fe-submit">Đăng nhập</button>
            </form>

            <div style="text-align:center;margin-top:20px;font-size:13.5px;color:#64748B">
                Chưa có tài khoản? <a href="{{ ($is_center_domain ?? false) ? '/dang-ky' : '/center/dang-ky' }}" style="color:#2563EB;font-weight:600;text-decoration:none">Đăng ký miễn phí</a>
            </div>
        </div>
    </div>
</div>
@stop

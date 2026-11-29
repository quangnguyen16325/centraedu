@extends('center.frontend_master')

@section('title', 'Đổi mật khẩu bắt buộc')

@section('content')
<section style="min-height:calc(100vh - 64px);background:#f5f7fb;padding:56px 16px">
    <div style="max-width:480px;margin:0 auto;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:28px;box-shadow:0 16px 36px rgba(15,23,42,.08)">
        <div style="width:54px;height:54px;border-radius:12px;background:#ecfdf5;color:#059669;display:flex;align-items:center;justify-content:center;margin-bottom:18px">
            <i class="fa-solid fa-lock" style="font-size:22px"></i>
        </div>
        <h1 style="font-size:22px;font-weight:800;margin-bottom:8px;color:#111827">Thiết lập mật khẩu mới</h1>
        <p style="font-size:14px;color:#6b7280;line-height:1.6;margin-bottom:22px">
            Tài khoản tạm của bạn đã được xác thực. Vui lòng tạo mật khẩu chính thức để mở khóa dashboard và không gian học tập.
        </p>

        @if(session('flash_message'))
            <div style="background:#ecfdf5;border:1px solid #a7f3d0;color:#065f46;border-radius:8px;padding:10px 12px;font-size:13px;margin-bottom:14px">
                {{ session('flash_message') }}
            </div>
        @endif

        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;border-radius:8px;padding:10px 12px;font-size:13px;margin-bottom:14px">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $postUrl }}">
            @csrf
            <div style="margin-bottom:14px">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:6px">Mật khẩu mới</label>
                <input type="password" name="password" required minlength="6"
                       style="width:100%;padding:13px 14px;border:1px solid #d1d5db;border-radius:10px;outline:none">
            </div>
            <div style="margin-bottom:18px">
                <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:6px">Nhập lại mật khẩu mới</label>
                <input type="password" name="password_confirmation" required minlength="6"
                       style="width:100%;padding:13px 14px;border:1px solid #d1d5db;border-radius:10px;outline:none">
            </div>
            <button type="submit" style="width:100%;padding:13px 18px;border:none;border-radius:10px;background:#059669;color:#fff;font-weight:800;cursor:pointer">
                Lưu và vào học
            </button>
        </form>
    </div>
</section>
@endsection

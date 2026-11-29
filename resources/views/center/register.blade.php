@extends('center.frontend_master')
@section('title', 'Đăng ký tài khoản')
@section('content')
<div style="min-height:calc(100vh - 200px);display:flex;align-items:center;justify-content:center;padding:48px 24px;background:linear-gradient(135deg,#f0f4ff,#e0e7ff)">
    <div style="width:100%;max-width:440px">
        <div style="text-align:center;margin-bottom:28px">
            <h1 style="font-size:28px;font-weight:800;color:var(--text);margin-bottom:4px">Tạo tài khoản</h1>
            <p style="color:var(--text-muted);font-size:14px">Đăng ký miễn phí để bắt đầu học</p>
        </div>

        <div style="background:#fff;border-radius:12px;box-shadow:var(--shadow);padding:32px;border:1px solid var(--border)">
            @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#991b1b">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
            @endif

            <form method="POST" action="{{ ($is_center_domain ?? false) ? '/dang-ky' : '/center/dang-ky' }}">
                @csrf
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px">Họ và tên <span style="color:#ef4444">*</span></label>
                    <input type="text" name="ho_ten" value="{{ old('ho_ten') }}" required
                           style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius);padding:0 14px;font-size:14px;outline:none;transition:var(--transition)"
                           onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(37,99,235,.1)'"
                           onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'"
                           placeholder="Nguyễn Văn A">
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px">Email <span style="color:#ef4444">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius);padding:0 14px;font-size:14px;outline:none;transition:var(--transition)"
                           onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(37,99,235,.1)'"
                           onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'"
                           placeholder="email@example.com">
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px">Số điện thoại</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius);padding:0 14px;font-size:14px;outline:none;transition:var(--transition)"
                           onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(37,99,235,.1)'"
                           onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'"
                           placeholder="0901234567">
                </div>
                <div style="margin-bottom:16px">
                    <label style="display:block;font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px">Mật khẩu <span style="color:#ef4444">*</span></label>
                    <input type="password" name="password" required minlength="6"
                           style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius);padding:0 14px;font-size:14px;outline:none;transition:var(--transition)"
                           onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(37,99,235,.1)'"
                           onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'"
                           placeholder="Ít nhất 6 ký tự">
                </div>
                <div style="margin-bottom:20px">
                    <label style="display:block;font-size:13px;font-weight:600;color:var(--text);margin-bottom:6px">Xác nhận mật khẩu <span style="color:#ef4444">*</span></label>
                    <input type="password" name="password_confirmation" required
                           style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius);padding:0 14px;font-size:14px;outline:none;transition:var(--transition)"
                           onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(37,99,235,.1)'"
                           onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'"
                           placeholder="Nhập lại mật khẩu">
                </div>
                <button type="submit" class="btn-ud-primary" style="width:100%;height:48px;font-size:15px;border-radius:var(--radius)">
                    Đăng ký
                </button>
            </form>

            <div style="text-align:center;margin-top:20px;font-size:13px;color:var(--text-muted)">
                Đã có tài khoản? <a href="{{ ($is_center_domain ?? false) ? '/dang-nhap' : '/center/dang-nhap' }}" style="color:var(--primary);font-weight:600">Đăng nhập</a>
            </div>
        </div>
    </div>
</div>
@stop

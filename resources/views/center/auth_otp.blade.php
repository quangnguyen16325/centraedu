@extends('center.frontend_master')

@section('title', 'Xác thực OTP')

@section('content')
<section style="min-height:calc(100vh - 64px);background:#f5f7fb;padding:56px 16px">
    <div style="max-width:460px;margin:0 auto;background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:28px;box-shadow:0 16px 36px rgba(15,23,42,.08)">
        <div style="width:54px;height:54px;border-radius:12px;background:#eff6ff;color:#2563eb;display:flex;align-items:center;justify-content:center;margin-bottom:18px">
            <i class="fa-solid fa-envelope-circle-check" style="font-size:24px"></i>
        </div>
        <h1 style="font-size:22px;font-weight:800;margin-bottom:8px;color:#111827">Xác thực Email OTP</h1>
        <p style="font-size:14px;color:#6b7280;line-height:1.6;margin-bottom:22px">
            Nhập mã OTP đã gửi đến email <strong>{{ $student->email }}</strong>. Khi nhập đủ 6 ký tự, hệ thống sẽ tự động xác thực.
        </p>

        @if($errors->any())
            <div style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;border-radius:8px;padding:10px 12px;font-size:13px;margin-bottom:14px">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ $postUrl }}" id="otpForm">
            @csrf
            <input type="text" name="otp" id="otpInput" value="{{ old('otp') }}" inputmode="numeric" maxlength="6" autocomplete="one-time-code"
                   style="width:100%;height:58px;border:2px solid #d1d5db;border-radius:10px;text-align:center;font-size:24px;font-weight:800;letter-spacing:10px;outline:none"
                   autofocus>
            <button type="submit" style="width:100%;margin-top:16px;padding:13px 18px;border:none;border-radius:10px;background:#2563eb;color:#fff;font-weight:800;cursor:pointer">
                Xác thực
            </button>
        </form>
    </div>
</section>
@endsection

@section('scripts')
<script>
const otpInput = document.getElementById('otpInput');
const otpForm = document.getElementById('otpForm');
let submitted = false;

otpInput.addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 6);

    if (this.value.length === 6 && !submitted) {
        submitted = true;
        otpForm.submit();
    }
});
</script>
@endsection

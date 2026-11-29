@extends('center.frontend_master')
@section('title', 'Thanh toán thành công — ' . setting('center.name', 'Centra Edu'))
@section('content')
<section style="min-height:calc(100vh - 64px);display:flex;align-items:center;justify-content:center;background:#f7f8fb;padding:48px 16px">
    <div style="width:100%;max-width:360px;text-align:center;background:#fff;border:1px solid #e5e7eb;border-radius:18px;padding:42px 30px;box-shadow:0 18px 48px rgba(15,23,42,.10)">
        <div style="width:112px;height:112px;border-radius:50%;border:8px solid #16a34a;display:flex;align-items:center;justify-content:center;margin:0 auto 22px;color:#16a34a;font-size:54px;line-height:1">
            <i class="fa-solid fa-check"></i>
        </div>
        <h1 style="font-size:22px;font-weight:800;color:#111827;margin:0 0 12px">Thanh toán thành công</h1>
        @if(!empty($orderCode))
            <div style="font-size:13px;color:#64748b;margin-bottom:10px">Mã đơn: <strong style="color:#1d4ed8">{{ $orderCode }}</strong></div>
        @endif
        <p style="font-size:15px;color:#4b5563;margin:0">
            Về lại trang đăng nhập sau <span id="successCountdown" style="font-weight:800;color:#111827">2</span> giây
        </p>
    </div>
</section>
@section('scripts')
<script>
(function() {
    let seconds = 2;
    const el = document.getElementById('successCountdown');
    const loginUrl = '{{ $loginUrl }}';

    const timer = setInterval(function() {
        seconds -= 1;
        if (el) {
            el.textContent = Math.max(seconds, 0);
        }

        if (seconds <= 0) {
            clearInterval(timer);
            window.location.href = loginUrl;
        }
    }, 1000);
})();
</script>
@endsection
@stop

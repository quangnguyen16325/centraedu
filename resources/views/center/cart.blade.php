@extends('center.frontend_master')
@section('title', 'Giỏ hàng')
@section('content')
<div class="container-ud" style="padding-top:32px;padding-bottom:48px;min-height:60vh">
    <h1 style="font-size:28px;font-weight:800;margin-bottom:24px">Giỏ hàng <span style="font-size:16px;font-weight:400;color:var(--text-muted)">({{ count($courses) }} khóa học)</span></h1>

    @if(session('flash_message'))
    <div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#065f46">
        ✓ {{ session('flash_message') }}
    </div>
    @endif

    @if(count($courses) == 0)
    <div style="text-align:center;padding:80px 20px">
        <div style="font-size:64px;margin-bottom:16px">🛒</div>
        <h3 style="font-weight:700;margin-bottom:8px">Giỏ hàng trống</h3>
        <p style="color:var(--text-muted);margin-bottom:24px">Hãy khám phá các khóa học và thêm vào giỏ hàng</p>
        <a href="{{ $centerBase }}/khoa-hoc" class="btn-ud-primary" style="padding:12px 28px;font-size:15px">Khám phá khóa học</a>
    </div>
    @else
    <div style="display:grid;grid-template-columns:1fr 340px;gap:32px">
        {{-- Cart Items --}}
        <div>
            @foreach($courses as $c)
            <div style="display:flex;gap:16px;padding:16px 0;border-bottom:1px solid var(--border)">
                <div style="width:120px;height:68px;border-radius:var(--radius);background:#dbeafe;flex-shrink:0;display:flex;align-items:center;justify-content:center;overflow:hidden">
                    @if(!empty($c->thumbnail_url))
                        <img src="{{ $c->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <i class="fa-solid fa-graduation-cap" style="font-size:24px;color:var(--primary-light)"></i>
                    @endif
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:15px;font-weight:700;line-height:1.3;margin-bottom:4px">{{ $c->ten }}</div>
                    @if($c->program_name)
                    <div style="font-size:12px;color:var(--text-light)">{{ $c->program_name }}</div>
                    @endif
                </div>
                <div style="text-align:right;flex-shrink:0">
                    <div style="font-size:16px;font-weight:800;color:var(--primary)">{{ number_format($c->hoc_phi ?? 0) }}₫</div>
                    <form method="POST" action="{{ $centerBase }}/gio-hang/xoa/{{ $c->id }}" style="margin-top:8px">
                        @csrf
                        <button type="submit" style="background:none;border:none;color:#ef4444;font-size:13px;cursor:pointer;font-weight:500">
                            <i class="fa-solid fa-trash"></i> Xóa
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Order Summary --}}
        <div>
            <div style="background:#fff;border:1px solid var(--border);border-radius:12px;padding:24px;position:sticky;top:80px">
                <h3 style="font-size:16px;font-weight:700;margin-bottom:16px;color:var(--text-muted)">Tổng cộng</h3>

                {{-- Coupon input --}}
                <div style="margin-bottom:16px">
                    <div style="display:flex;gap:6px">
                        <input type="text" id="couponInput" placeholder="Nhập mã giảm giá"
                            style="flex:1;padding:10px 12px;border:2px solid var(--border);border-radius:8px;font-size:13px;outline:none;font-family:inherit;box-sizing:border-box"
                            onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'">
                        <button onclick="applyCoupon()" style="padding:10px 16px;background:var(--primary);color:#fff;border:none;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;white-space:nowrap">Áp dụng</button>
                    </div>
                    <div id="couponMsg" style="font-size:12px;margin-top:6px;display:none"></div>
                </div>

                <div style="display:flex;justify-content:space-between;font-size:14px;margin-bottom:8px;color:var(--text-muted)">
                    <span>Tạm tính</span>
                    <span>{{ number_format($total) }}₫</span>
                </div>
                <div id="discountRow" style="display:none;justify-content:space-between;font-size:14px;margin-bottom:8px;color:#10b981">
                    <span>Giảm giá <span id="discountCode" style="font-weight:600"></span></span>
                    <span>-<span id="discountAmount">0</span>₫</span>
                </div>
                <div style="border-top:2px solid var(--border);padding-top:12px;margin-bottom:20px;display:flex;justify-content:space-between">
                    <span style="font-size:16px;font-weight:800">Thanh toán</span>
                    <span id="finalTotal" style="font-size:24px;font-weight:900;color:var(--primary)">{{ number_format($total) }}₫</span>
                </div>

                <form method="GET" action="{{ $centerBase }}/mua-hang" id="checkoutForm">
                    <input type="hidden" name="coupon" id="couponCodeHidden" value="">
                    <button type="submit" class="btn-ud-primary" style="width:100%;height:48px;font-size:15px;border-radius:var(--radius);cursor:pointer">
                        Thanh toán
                    </button>
                </form>
                <div style="text-align:center;margin-top:12px">
                    <a href="{{ $centerBase }}/khoa-hoc" style="font-size:13px;color:var(--primary);font-weight:500">Tiếp tục mua sắm</a>
                </div>
            </div>
        </div>
    </div>

    <script>
    function applyCoupon(){
        const code = document.getElementById('couponInput').value.trim();
        const msg = document.getElementById('couponMsg');
        const discountRow = document.getElementById('discountRow');
        const couponCodeHidden = document.getElementById('couponCodeHidden');

        if(!code){ msg.style.display='block'; msg.style.color='#ef4444'; msg.textContent='Vui lòng nhập mã giảm giá'; return; }
        msg.style.display='block'; msg.style.color='var(--text-muted)'; msg.textContent='Đang kiểm tra...';
        fetch('{{ $centerBase }}/coupon/validate', {
            method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
            body:JSON.stringify({code})
        }).then(r=>r.json()).then(d=>{
            if(!d.ok){
                msg.style.color='#ef4444';
                msg.textContent=d.msg;
                discountRow.style.display='none';
                couponCodeHidden.value='';
                document.getElementById('finalTotal').textContent=Number(d.final_total || {{ $total }}).toLocaleString()+'₫';

                return;
            }

            msg.style.color='#10b981';
            msg.textContent=d.message;
            discountRow.style.display='flex';
            document.getElementById('discountCode').textContent='('+d.coupon_code+')';
            document.getElementById('discountAmount').textContent=Number(d.discount_amount).toLocaleString();
            document.getElementById('finalTotal').textContent=Number(d.final_total).toLocaleString()+'₫';
            couponCodeHidden.value=d.coupon_code;
        }).catch(()=>{ msg.style.color='#ef4444'; msg.textContent='Lỗi kết nối'; });
    }
    </script>
    </div>
    @endif
</div>

@section('styles')
<style>
@media(max-width:768px) {
    div[style*="grid-template-columns:1fr 340px"] { grid-template-columns:1fr !important; }
}
</style>
@endsection
@stop
